<?php

namespace App\Http\Controllers;

use App\Mail\UserCreatedMail;
use App\Models\Admins;
use App\Models\Answers;
use App\Models\chatCreated;
use App\Models\CMS;
use App\Models\Collections;
use App\Models\Contact;
use App\Models\User;
use App\Models\UserAnswers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use App\Models\Transactions;
use App\Models\Subjects;
use App\Models\Subscriptions;
use App\Models\Contacts;
use App\Models\Frequencies;
use App\Models\Layers;
use App\Models\Meditations;
use App\Models\Notes;
use App\Models\Notifications;
use App\Models\Questions;
use App\Models\Quizs;
use App\Models\ScentOfTheDays;
use App\Models\Scents;
use App\Models\ScentsMeta;
use App\Models\WeeklyScentRecommendations;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Mail;
use App\Models\FragranceFamilies;
use App\Models\LikeDislike;


class AdminController extends Controller
{
    public function login()
    {
        if (session('admin_id')) {
            return redirect()->back();
        }

        $title = "Login";

        $data = compact("title");

        return view("admin.login")->with($data);
    }

    public function loginCheck(Request $request)
    {
        $request->validate([
            "email" => "required|email",
            "password" => "required|min:9",
        ]);

        try {
            $emailCheck = $request->email;
            $passwordCheck = $request->password;

            $admin = Admins::where("email", $emailCheck)->first();

            if ($admin) {
                if (Hash::check($passwordCheck, $admin->password)) {
                    session()->put('admin_id', $admin->id);

                    return redirect()->route("admin.dashboard")->with("success", "Logged in Successfully");
                } else {
                    return redirect()->back()->with("error", "Incorrect Password");
                }
            } else {
                return redirect()->back()->with("error", "Email Doesn't Exists");
            }
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something Went Wrong!");
        }
    }

    public function logout()
    {
        session()->forget('admin_id');

        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }

    public function dashboard()
    {
        $title = "Dashboard";

        $userCount = User::count();

        $scentCount = Scents::count();

        $noteCount = Notes::count();

        $fragranceCount = FragranceFamilies::count();

        $data = compact("title", "userCount", "scentCount", "fragranceCount", "noteCount");

        return view("admin.index")->with($data);
    }

    public function adminProfile()
    {
        $title = "Admin Profile";

        $admin = Admins::findOrFail(session('admin_id'));

        $data = compact("title", "admin");

        return view("admin.profile.profile")->with($data);
    }

    public function updateAdmin(Request $request, $id)
    {
        $admin = Admins::findOrFail($id);

        // Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        try {
            // Update the user data
            $admin->name = $request->name;
            $admin->email = $request->email;

            // If password is provided, update it
            if ($request->filled('password')) {
                $admin->password = Hash::make($request->password);
            }

            $admin->save();

            return redirect()->route('admin.dashboard')->with('success', 'Admin updated successfully.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function userManagement()
    {
        $title = "User Management";

        $list = User::get();

        $data = compact("title", "list");
        return view("admin.user.index")->with($data);
    }

    public function addUser()
    {
        $title = "Add User";

        $data = compact("title");

        return view("admin.user.add")->with($data);
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|email|unique:users,email",
            "preferences" => "required",
            "phone_number" => "required",
            "password" => "required|string|min:9|confirmed",
        ]);

        try {
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->preferences = $request->preferences;
            $user->phone_number = $request->phone_number;
            $user->status = $request->status;
            $password = $request->password;
            $user->password = Hash::make($request->password);

            if (!empty($request->profile_picture)) {
                $fileName = Str::random(16) . Carbon::now()->format("s") . '.' . $request->profile_picture->extension();
                $request->profile_picture->move(public_path('user'), $fileName);

                $user->profile_picture = $fileName;
            }

            $user->save();


            Mail::to($user->email)->send(new UserCreatedMail($user, $password));

            return redirect()->route("admin.user.management")->with("success", "User created successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function editUser($id)
    {
        $title = "Edit User";

        $user = User::find($id);

        $data = compact("title", "user");

        return view("admin.user.edit")->with($data);
    }

    public function updateUser(Request $request, $id)
    {
        $request->validate([
            "name" => "required|string|max:255",
            // "email" => "required|email|unique:users,email," . $id,
            "preferences" => "required",
            "password" => "nullable",
            "confirm_password" => "nullable|same:password",
            "profile_picture" => "nullable",
        ]);

        try {
            $user = User::findOrFail($id);
            $user->name = $request->name;
            // $user->email = $request->email;
            $user->preferences = $request->preferences;
            $user->status = $request->status;
            $user->phone_number = $request->phone_number;

            if ($request->hasFile('profile_picture')) {

                if ($user->profile_picture && file_exists(public_path('user/' . $user->profile_picture))) {
                    unlink(public_path('user/' . $user->profile_picture));
                }

                $fileName = Str::random(16) . Carbon::now()->format("s") . '.' . $request->profile_picture->extension();
                $request->profile_picture->move(public_path('user'), $fileName);

                $user->profile_picture = $fileName;
            }

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            return redirect()->route("admin.user.management")->with("success", "User updated successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    // public function userDetails($id)
    // {
    //     $title = "User Details";

    //     $userDetails = user::with("subjectInfo", "frequencyInfo", "subscriptionInfo")->find($id);
    //     // dd($userDetails);

    //     // Decode subject_title if it is a JSON string
    //     $userDetails->subject_title = json_decode($userDetails->subject_title, true);

    //     $meditations = Meditations::where("user_id", $id)->get();

    //     $chats = ChatCreated::with("userInfo")->where("user_id", $id)->get();

    //     $data = compact("title", "userDetails", "meditations", "chats");

    //     return view("admin.user.profile")->with($data);
    // }


    public function userDetails($id)
    {
        $title = "User Details";

        $userDetails = user::find($id);

        // $userDetails->subject_title = json_decode($userDetails->subject_title, true);

        $collections = Collections::with("fragranceFamily")->where("user_id", $id)->get();

        $notes = Notes::all()->keyBy('id');

        $scentOfTheDays = ScentOfTheDays::with("user", "collection")->where("user_id", $id)->get();

        $layers = Layers::with("collection")->where("user_id", $id)->get();

        $weeklyRecommendations = WeeklyScentRecommendations::with('collection')
            ->where('user_id', $id)
            ->latest()
            ->take(2)
            ->get();

        $useranswers = UserAnswers::where("user_id", $id)->latest()->take(15)->get();

        $data = compact("title", "userDetails", "useranswers", "collections", "notes", "scentOfTheDays", "layers", "weeklyRecommendations");

        return view("admin.user.profile")->with($data);
    }

    public function deleteUser($id)
    {
        try {
            $user = User::findOrFail($id);

            $user->status = 0;
            $user->save();


            return redirect()->back()->with("success", "User status have been changed successfully.");
        } catch (\Throwable $th) {

            Log::error($th);
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }























    public function quizManagement()
    {
        $title = "User Management";

        $list = Quizs::get();

        $data = compact("title", "list");

        return view("admin.quiz.index")->with($data);
    }

    public function addQuiz()
    {
        $title = "Add Quiz";

        $data = compact("title");

        return view("admin.quiz.add")->with($data);
    }

    public function storeQuiz(Request $request)
    {
        $request->validate([
            "title" => "required|string|max:255",
        ]);

        try {
            $quiz = new Quizs();
            $quiz->title = $request->title;
            $quiz->save();

            return redirect()->route("admin.quiz.management")->with("success", "Quiz created successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function editQuiz($id)
    {
        $title = "Edit Quiz";

        $quiz = Quizs::find($id);

        $data = compact("title", "quiz");

        return view("admin.quiz.edit")->with($data);
    }

    public function updateQuiz(Request $request, $id)
    {
        $request->validate([
            "title" => "required|string|max:255",
        ]);

        try {
            $quiz = Quizs::findOrFail($id);
            $quiz->title = $request->title;

            $quiz->save();

            return redirect()->route("admin.quiz.management")->with("success", "Quiz updated successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function deleteQuiz($id)
    {
        try {
            $quiz = Quizs::findOrFail($id);
            $quiz->delete();

            return redirect()->back()->with("success", "Quiz status have been deteled successfully.");
        } catch (\Throwable $th) {

            Log::error($th);
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }




















    public function questionManagement()
    {
        $title = "Question Management";

        $list = Questions::with("quiz")->get();

        $data = compact("title", "list");

        return view("admin.question.index")->with($data);
    }

    public function addQuestion()
    {
        $title = "Add Question";

        $quizzes = Quizs::get();

        $data = compact("title", "quizzes");

        return view("admin.question.add")->with($data);
    }

    public function storeQuestion(Request $request)
    {
        $request->validate([
            "quiz_id" => "required",
            "question" => "required",

        ]);

        try {
            $question = new Questions();
            $question->quiz_id = $request->quiz_id;
            $question->question = $request->question;

            $question->save();

            return redirect()->route("admin.question.management")->with("success", "Question created successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function editQuestion($id)
    {
        $title = "Edit Question";

        $quiz = Questions::with("quiz")->find($id);

        $quizzes = Quizs::get();

        $data = compact("title", "quiz", "quizzes");

        return view("admin.question.edit")->with($data);
    }

    public function updateQuestion(Request $request, $id)
    {
        $request->validate([
            "quiz_id" => "required",
            "question" => "required",
        ]);

        try {
            $question = Questions::findOrFail($id);
            $question->quiz_id = $request->quiz_id;
            $question->question = $request->question;

            $question->save();

            return redirect()->route("admin.question.management")->with("success", "Question updated successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function deleteQuestion($id)
    {
        try {
            $question = Questions::findOrFail($id);
            $question->delete();

            return redirect()->back()->with("success", "Question status have been deteled successfully.");
        } catch (\Throwable $th) {

            Log::error($th);
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

























    public function answerManagement()
    {
        $title = "Answer Management";

        $list = Answers::with("question")->get();

        $data = compact("title", "list");

        return view("admin.answer.index")->with($data);
    }

    public function addAnswer()
    {
        $title = "Add Answer";

        $questions = Questions::get();

        $data = compact("title", "questions");

        return view("admin.answer.add")->with($data);
    }

    public function storeAnswer(Request $request)
    {
        $request->validate([
            "question_id" => "required",
            "answer" => "required",

        ]);

        try {
            $answer = new Answers();
            $answer->question_id = $request->question_id;
            $answer->answer = $request->answer;

            $answer->save();

            return redirect()->route("admin.answer.management")->with("success", "Answer created successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function editAnswer($id)
    {
        $title = "Edit Answer";

        $answer = Answers::with('question')->findOrFail($id);
        $questions = Questions::all();

        $data = compact('title', 'answer', 'questions');

        return view("admin.answer.edit")->with($data);
    }

    public function updateAnswer(Request $request, $id)
    {
        $request->validate([
            "question_id" => "required",
            "answer" => "required",
        ]);

        try {
            $answer = Answers::findOrFail($id);
            $answer->question_id = $request->question_id;
            $answer->answer = $request->answer;

            $answer->save();

            return redirect()->route("admin.answer.management")->with("success", "Answer updated successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function deleteAnswer($id)
    {
        try {
            $question = Answers::findOrFail($id);
            $question->delete();

            return redirect()->back()->with("success", "Answer status have been deteled successfully.");
        } catch (\Throwable $th) {

            Log::error($th);
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }




























    public function notesManagement()
    {
        $title = "Notes Management";

        $list = Notes::get();

        $data = compact("title", "list");

        return view("admin.notes.index")->with($data);
    }

    public function addNotes()
    {
        $title = "Add Notes";

        $data = compact("title");

        return view("admin.notes.add")->with($data);
    }

    public function storeNotes(Request $request)
    {
        $request->validate([
            "name" => "required",
            "image" => "required",
        ]);

        try {
            $note = new Notes();
            $note->name = $request->name;

            if (!empty($request->image)) {
                $fileName = Str::random(16) . Carbon::now()->format("s") . '.' . $request->image->extension();
                $request->image->move(public_path('note'), $fileName);
                $note->image = $fileName;
            }


            $note->save();

            return redirect()->route("admin.notes.management")->with("success", "Notes created successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function editNotes($id)
    {
        $title = "Edit Notes";

        $note = Notes::findOrFail($id);

        $data = compact('title', 'note');

        return view("admin.notes.edit")->with($data);
    }

    public function updateNotes(Request $request, $id)
    {
        $request->validate([
            "name" => "required",
            "image" => "required",
        ]);

        try {
            $note = Notes::findOrFail($id);
            $note->name = $request->name;

            if ($request->hasFile('image')) {

                if ($note->image && file_exists(public_path('note/' . $note->image))) {
                    unlink(public_path('note/' . $note->image));
                }

                $fileName = Str::random(16) . Carbon::now()->format("s") . '.' . $request->image->extension();
                $request->image->move(public_path('note'), $fileName);

                $note->image = $fileName;
            }

            $note->save();

            return redirect()->route("admin.notes.management")->with("success", "Notes updated successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function deleteNotes($id)
    {
        try {
            $note = Notes::findOrFail($id);
            $note->delete();

            return redirect()->back()->with("success", "Notes status have been deteled successfully.");
        } catch (\Throwable $th) {

            Log::error($th);
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }



    // public function showQuiz($id){
    //     $title = "Quiz Details";
    //     $quiz = Quizs::with(['questions.answers'])->findOrFail($id);
    //     $answers = Questions::with('answers')->findOrFail($id);

    //     return view('admin.quiz.details', compact('title', 'quiz', 'answers'));

    // }

    public function showQuiz($id)
    {
        $title = "Quiz Details";
        $quiz = Quizs::with(['questions.answers'])->findOrFail($id);
        return view('admin.quiz.details', compact('title', 'quiz'));
    }





































    public function fragranceManagement()
    {
        $title = "Fragnancelayers Management";

        $list = FragranceFamilies::get();

        $data = compact("title", "list");

        return view("admin.fragnance.index")->with($data);
    }

    public function addFragrance()
    {
        $title = "Add Fragrance";

        $data = compact("title");

        return view("admin.fragrance.add")->with($data);
    }

    public function storeFragrance(Request $request)
    {
        $request->validate([
            "name" => "required",
        ]);

        try {
            $fragrance = new FragranceFamilies();
            $fragrance->name = $request->name;

            $fragrance->save();

            return redirect()->route("admin.fragnance.management")->with("success", "Fragrance created successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function editFragrance($id)
    {
        $title = "Edit Fragrance";

        $fragrance = FragranceFamilies::findOrFail($id);

        $data = compact('title', 'fragrance');

        return view("admin.fragrance.edit")->with($data);
    }

    public function updateFragrance(Request $request, $id)
    {
        $request->validate([
            "name" => "required",
        ]);

        try {
            $fragrance = FragranceFamilies::findOrFail($id);
            $fragrance->name = $request->name;

            $fragrance->save();

            return redirect()->route("admin.fragnance.management")->with("success", "Fragrance updated successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function deleteFragrance($id)
    {
        try {
            $fragrance = FragranceFamilies::findOrFail($id);
            $fragrance->delete();

            return redirect()->back()->with("success", "Fragrance status have been deteled successfully.");
        } catch (\Throwable $th) {

            Log::error($th);
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }































































    public function scentManagement()
    {
        $title = "Scent Management";

        $list = Scents::with("metas")->get();

        $data = compact("title", "list");

        return view("admin.scent.index")->with($data);
    }

    public function addScent()
    {
        $title = "Add Scent";

        $notes =  Notes::get();

        $data = compact("title", "notes");

        return view("admin.scent.add")->with($data);
    }

    public function storeScent(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'winter' => 'required|integer|min:0|max:100',
            'summer' => 'required|integer|min:0|max:100',
            'autumn' => 'required|integer|min:0|max:100',
            'spring' => 'required|integer|min:0|max:100',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'release_date' => 'nullable',
        ]);

        try {
            $scent = new Scents();
            $scent->name = $request->name;
            $scent->brand_name = $request->brand_name;
            $scent->description = $request->description ?? null;
            $scent->winter = $request->winter ?? 0;
            $scent->summer = $request->summer ?? 0;
            $scent->autumn = $request->autumn ?? 0;
            $scent->spring = $request->spring ?? 0;
            $scent->release_date = $request->release_date;
            $scent->save();

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $filename = Str::random(16) . Carbon::now()->format("s") . '.' . $image->extension();
                    $image->move(public_path('scents'), $filename);

                    ScentsMeta::create([
                        'scent_id' => $scent->id,
                        'parent' => 'images',
                        'key' => 'image',
                        'value' => $filename,
                        'value2' => null,
                    ]);
                }
            }

            if ($request->has('notes')) {
                foreach ($request->notes as $noteName) {

                    $note = Notes::where("name", $noteName)->first();
                    $noteImage = $note->image;

                    ScentsMeta::create([
                        'scent_id' => $scent->id,
                        'parent' => 'notes',
                        'key' => 'note',
                        'value' => $noteName,
                        'value2' => $noteImage,
                    ]);
                }
            }

            return redirect()->route("admin.scent.management")->with("success", "Scent created successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function editScent($id)
    {
        $title = "Edit Scent";

        $scent = Scents::with("metas")->find($id);

        $notes =  Notes::get();

        $data = compact("title", "scent", "notes");

        return view("admin.scent.edit")->with($data);
    }

    public function updateScent(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'winter' => 'required|integer|min:0|max:100',
            'summer' => 'required|integer|min:0|max:100',
            'autumn' => 'required|integer|min:0|max:100',
            'spring' => 'required|integer|min:0|max:100',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'existing_image_ids' => 'array',
            'existing_image_ids.*' => 'integer',
            'release_date' => 'required',
        ]);

        try {
            $scent = Scents::findOrFail($id);

            // Update main scent fields
            $scent->name = $request->name;
            $scent->brand_name = $request->brand_name;
            $scent->description = $request->description ?? null;
            $scent->winter = $request->winter ?? 0;
            $scent->summer = $request->summer ?? 0;
            $scent->autumn = $request->autumn ?? 0;
            $scent->spring = $request->spring ?? 0;
            $scent->release_date = $request->release_date;
            $scent->save();

            // Handle removed images
            // Handle removed images
            if ($request->has('removed_image_ids')) {
                foreach ($request->removed_image_ids as $imageId) {
                    $meta = ScentsMeta::find($imageId);
                    if ($meta && $meta->parent === 'images') {
                        // Delete the file from public/scents/
                        $imagePath = public_path('scents/' . $meta->value);
                        if (file_exists($imagePath)) {
                            unlink($imagePath);
                        }
                        $meta->delete();
                    }
                }
            }


            // Handle newly uploaded images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $filename = Str::random(16) . Carbon::now()->format("s") . '.' . $image->extension();
                    $image->move(public_path('scents'), $filename);


                    ScentsMeta::create([
                        'scent_id' => $scent->id,
                        'parent' => 'images',
                        'key' => 'image',
                        'value' => $filename,
                        'value2' => null,
                    ]);
                }
            }

            // Update notes: delete old ones and add new
            $scent->metas()->where('parent', 'notes')->delete();
            if ($request->has('notes')) {
                foreach ($request->notes as $noteName) {
                    $note = Notes::where("name", $noteName)->first();

                    if ($note) {
                        ScentsMeta::updateOrCreate(
                            [
                                'scent_id' => $scent->id,
                                'parent' => 'notes',
                                'key' => 'note',
                                'value' => $noteName,
                            ],
                            [
                                'value2' => $note->image,
                            ]
                        );
                    }
                }
            }


            return redirect()->route("admin.scent.management")->with("success", "Scent updated successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function deleteScent($id)
    {
        try {
            $scent = Scents::findOrFail($id);
            $scent->delete();

            return redirect()->back()->with("success", "Scent have been deteled successfully.");
        } catch (\Throwable $th) {

            Log::error($th);
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }





























    public function addCollection()
    {
        $title = "Add Scent";

        $notes =  Notes::get();

        $data = compact("title", "notes");

        return view("admin.collection.add")->with($data);
    }

    public function storeCollection(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'winter' => 'required|integer|min:0|max:100',
            'summer' => 'required|integer|min:0|max:100',
            'autumn' => 'required|integer|min:0|max:100',
            'spring' => 'required|integer|min:0|max:100',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            $scent = new Collections();
            $scent->name = $request->name;
            $scent->brand_name = $request->brand_name;
            $scent->description = $request->description ?? null;
            $scent->winter = $request->winter ?? 0;
            $scent->summer = $request->summer ?? 0;
            $scent->autumn = $request->autumn ?? 0;
            $scent->spring = $request->spring ?? 0;
            $scent->save();

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $filename = Str::random(16) . Carbon::now()->format("s") . '.' . $image->extension();
                    $image->move(public_path('scents'), $filename);

                    ScentsMeta::create([
                        'scent_id' => $scent->id,
                        'parent' => 'images',
                        'key' => 'image',
                        'value' => $filename,
                        'value2' => null,
                    ]);
                }
            }

            if ($request->has('notes')) {
                foreach ($request->notes as $noteName) {

                    $note = Notes::where("name", $noteName)->first();
                    $noteImage = $note->image;

                    ScentsMeta::create([
                        'scent_id' => $scent->id,
                        'parent' => 'notes',
                        'key' => 'note',
                        'value' => $noteName,
                        'value2' => $noteImage,
                    ]);
                }
            }

            return redirect()->route("admin.scent.management")->with("success", "Scent created successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function editCollection($id)
    {
        $title = "Edit Scent";

        $scent = Collections::with("metas")->find($id);

        $notes =  Notes::get();

        $data = compact("title", "scent", "notes");

        return view("admin.scent.edit")->with($data);
    }

    public function updateCollection(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'winter' => 'required|integer|min:0|max:100',
            'summer' => 'required|integer|min:0|max:100',
            'autumn' => 'required|integer|min:0|max:100',
            'spring' => 'required|integer|min:0|max:100',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'existing_image_ids' => 'array',
            'existing_image_ids.*' => 'integer',
        ]);

        try {
            $scent = Scents::findOrFail($id);

            // Update main scent fields
            $scent->name = $request->name;
            $scent->brand_name = $request->brand_name;
            $scent->description = $request->description ?? null;
            $scent->winter = $request->winter ?? 0;
            $scent->summer = $request->summer ?? 0;
            $scent->autumn = $request->autumn ?? 0;
            $scent->spring = $request->spring ?? 0;
            $scent->save();

            // Handle removed images
            // Handle removed images
            if ($request->has('removed_image_ids')) {
                foreach ($request->removed_image_ids as $imageId) {
                    $meta = ScentsMeta::find($imageId);
                    if ($meta && $meta->parent === 'images') {
                        // Delete the file from public/scents/
                        $imagePath = public_path('scents/' . $meta->value);
                        if (file_exists($imagePath)) {
                            unlink($imagePath);
                        }
                        $meta->delete();
                    }
                }
            }


            // Handle newly uploaded images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $filename = Str::random(16) . Carbon::now()->format("s") . '.' . $image->extension();
                    $image->move(public_path('scents'), $filename);


                    ScentsMeta::create([
                        'scent_id' => $scent->id,
                        'parent' => 'images',
                        'key' => 'image',
                        'value' => $filename,
                        'value2' => null,
                    ]);
                }
            }

            // Update notes: delete old ones and add new
            $scent->metas()->where('parent', 'notes')->delete();
            if ($request->has('notes')) {
                foreach ($request->notes as $noteName) {
                    $note = Notes::where("name", $noteName)->first();

                    if ($note) {
                        ScentsMeta::updateOrCreate(
                            [
                                'scent_id' => $scent->id,
                                'parent' => 'notes',
                                'key' => 'note',
                                'value' => $noteName, // This identifies the existing row
                            ],
                            [
                                'value2' => $note->image,
                            ]
                        );
                    }
                }
            }


            return redirect()->route("admin.scent.management")->with("success", "Scent updated successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }











    public function collectionManagement()
    {
        $title = "Collection Management";

        // Get all user IDs that have collections
        $userIds = Collections::distinct('user_id')->pluck('user_id');

        $users = User::whereIn('id', $userIds)
            ->get()
            ->map(function ($user) {
                // Directly query collections for this user
                $collections = Collections::where('user_id', $user->id)
                    ->get();

                $user->collections_count = $collections->count();
                $user->brands = $collections->pluck('brand')
                    ->unique()
                    ->values()
                    ->toArray();
                return $user;
            });

        return view("admin.collection.index", compact("title", "users"));
    }

    

    public function viewCollections($userId)
{
    $user = User::findOrFail($userId);
    $collections = Collections::where('user_id', $userId)
                   ->with('fragranceFamily')
                   ->orderBy('created_at', 'desc')
                   ->get();
    
    $notes = Notes::all()->keyBy('id');
    
    $title = "Collections for " . $user->name;
    return view('admin.collection.detail', compact('title', 'user', 'collections', 'notes'));
}
    // public function collectionManagement()
    // {
    //     $title = "Collection Management";

    //     $collections = Collections::with("fragranceFamily")->get();

    //     $notes = Notes::all()->keyBy('id');

    //     $data = compact("title", "collections", "notes");

    //     return view("admin.collection.index")->with($data);
    // }

    public function deleteCollection($id)
    {
        try {
            $scent = Collections::findOrFail($id);

            $user = $scent->user;
            $scent->delete();

            $notification = new Notifications();
            $notification->role = "user";
            $notification->user_id = $user->id;
            $notification->title = "Collection Deleted";
            $notification->description = "Your collection has been deleted successfully by admin.";
            $notification->status = 0;
            $notification->created_at = now();
            $notification->updated_at = now();
            $notification->save();

            return redirect()->back()->with("success", "Colection have been deteled successfully.");
        } catch (\Throwable $th) {

            Log::error($th);
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

















    public function viewSotd($userId)
    {
        $user = User::findOrFail($userId);

        $sotdEntries = ScentOfTheDays::where('user_id', $userId)
            ->with('collection')
            ->orderBy('date', 'desc')
            ->get();

        $title = "SOTD Entries for " . $user->name;
        return view('admin.sotd.details', compact('title', 'user', 'sotdEntries'));
    }





    public function sotdManagement()
    {
        $title = "Scent Of The Day Management";

        $users = User::whereHas('scentOfTheDays')
            ->withCount('scentOfTheDays')
            ->with(['scentOfTheDays' => function ($query) {
                $query->select('user_id', 'collection_id')
                    ->with('collection:id,brand');
            }])
            ->get()
            ->map(function ($user) {
                // Extract unique brands from collections
                $brands = $user->scentOfTheDays
                    ->pluck('collection.brand')
                    ->unique()
                    ->filter()
                    ->values()
                    ->toArray();

                $user->brands = $brands;
                return $user;
            });

        return view("admin.sotd.index", compact("title", "users"));
    }


    //    public function sotdManagement()
    //     {
    //         $title = "Sent Of The Day Management";

    //         $scentOfTheDays = ScentOfTheDays::with("user", "collection")->get();

    //         $data = compact("title", "scentOfTheDays");

    //         return view("admin.sotd.index")->with($data);
    //     }

    public function deleteSotd($id)
    {
        try {
            $scent = ScentOfTheDays::findOrFail($id);

            $user = $scent->user;

            $scent->delete();

            $notification = new Notifications();
            $notification->role = "user";
            $notification->user_id = $user->id;
            $notification->title = "SOTD Deleted";
            $notification->description = "Your Scent of the Day has been deleted successfully by admin.";
            $notification->status = 0;
            $notification->created_at = now();
            $notification->updated_at = now();
            $notification->save();

            return redirect()->back()->with("success", "SOTD have been deteled successfully.");
        } catch (\Throwable $th) {

            Log::error($th);
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }





























    // public function layerManagement()
    // {
    //     $title = "Layer Management";

    //     $layers = Layers::with("collection","user")->get();
    //     $data = compact("title", "layers");

    //     return view("admin.layer.index")->with($data);
    // }

    public function layerManagement()
    {
        $title = "Layer Management";
        $users = User::with(['layers'])
            ->has('layers')
            ->withCount('layers')
            ->get();

        return view('admin.layer.index', compact('title', 'users'));
    }
    public function userLayers($userId)
    {
        $user = User::with(['layers' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }])->findOrFail($userId);

        $user->layers->each(function ($layer) {
            $layer->brand_name = json_decode($layer->brand_name, true) ?? [];
        });
        $title = "User Layers: " . $user->name;
        return view('admin.layer.details', compact('title', 'user'));
    }

    public function deleteLayer($id)
    {
        try {
            $scent = Layers::findOrFail($id);

            $user = $scent->user;

            $scent->delete();


            $notification = new Notifications();
            $notification->role = "user";
            $notification->user_id = $user->id;
            $notification->title = "Layer Deleted";
            $notification->description = "Your layer has been deleted successfully by admin.";
            $notification->status = 0;
            $notification->created_at = now();
            $notification->updated_at = now();
            $notification->save();

            return redirect()->back()->with("success", "Layer have been deteled successfully.");
        } catch (\Throwable $th) {

            Log::error($th);
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }


    // public function userLdssdsdayers($userId)
    // {
    //     $user = User::with(['layers' => function($query) {
    //         $query->orderBy('created_at', 'desc');
    //     }])->findOrFail($userId);

    //     $user->layers->each(function($layer) {
    //         $layer->brand_name = json_decode($layer->brand_name, true) ?? [];
    //     });
    //     $title = "User Layers: " . $user->name;
    //     return view('admin.layer.details', compact('title', 'user'));
    // }

    public function userTrays($userId)
    {
        $user = User::findOrFail($userId);

        $trays = Collections::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $title = "User Trays: " . $user->name;
        return view('admin.tray.detail', compact('title', 'user', 'trays'));
    }




















    public function layerManasadgement()
    {
        $title = "Layer Management";
        $users = User::with(['layers'])
            ->has('layers')
            ->withCount('layers')
            ->get();

        return view('admin.layer.index', compact('title', 'users'));
    }

    public function trayManagement()
    {
        $title = "Tray Management";

        $users = DB::table('users')
            ->select(
                'users.*',
                DB::raw('(SELECT COUNT(*) FROM collections WHERE collections.user_id = users.id) as collection_count')
            )
            ->orderBy('users.created_at', 'desc')
            ->get()
            ->map(function ($user) {
                $user->collections = Collections::where('user_id', $user->id)->get();
                return $user;
            });

        return view("admin.tray.index", compact("title", "users"));
    }



    //   public function trayManagement()
    //     {
    //         $title = "Tray Management";
    //         $weeklyRecommendations = WeeklyScentRecommendations::with('collection')->latest()->get();
    //         dd($weeklyRecommendations);
    //         $data = compact("title", "weeklyRecommendations");
    //         return view("admin.tray.index")->with($data);
    //     }

    public function deleteTray($id)
    {
        try {
            $trays = WeeklyScentRecommendations::findOrFail($id);
            $trays->delete();

            return redirect()->back()->with("success", "Tray have been deteled successfully.");
        } catch (\Throwable $th) {

            Log::error($th);
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }













































    public function leadManagement()
    {
        $title = "Contact Leads";

        $list = Contacts::latest()->get();

        $data = compact("title", "list");

        return view("admin.leads.index")->with($data);
    }

    public function leadDetail($id)
    {
        $title = "Contact Details";

        $leadDetails = Contacts::find($id);

        $data = compact("title", "leadDetails");

        return view("admin.leads.detail")->with($data);
    }

    public function leadDelete($id)
    {
        $delete = Contacts::find($id);

        $delete->delete();

        return redirect()->back()->with("success", "Contact Lead Has Been Deleted Successfully!");
    }

    public function terms()
    {
        $title = "Terms & Conditions";

        $item = CMS::find(1);

        $data = compact("title", "item");

        return view("admin.cms.term")->with($data);
    }

    public function updateTerms(Request $request)
    {
        $request->validate([
            "value" => "required",
        ]);

        try {

            $item        = CMS::find(1);
            $item->terms = $request->value;
            $item->save();

            return redirect()->route("admin.terms")->with("success", "Terms & Conditions has been updated successfully !");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function privacy()
    {
        $title = "Privacy Policy";

        $item = CMS::find(1);

        $data = compact("title", "item");

        return view("admin.cms.privacy")->with($data);
    }

    public function updatePrivacy(Request $request)
    {
        $request->validate([
            "value" => "required",
        ]);

        try {

            $item        = CMS::find(1);
            $item->privacy = $request->value;
            $item->save();

            return redirect()->route("admin.privacy")->with("success", "Privacy Policy has been updated successfully !");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function notificationManagement()
    {
        $title = "Notification Management";

        $list = Notifications::where("role", "all")->latest()->get();

        $data = compact("title", "list");

        return view("admin.notification.index")->with($data);
    }

    public function addNotification()
    {
        $title = "Add Notification";

        $data = compact("title");

        return view("admin.notification.add")->with($data);
    }

    public function storeNotifications(Request $request)
    {

        $request->validate([
            "name" => "required",
            "description" => "required",
        ]);

        try {

            $new = new Notifications;
            $new->title = $request->name;
            $new->role = "all";
            $new->description = $request->description;
            $new->save();

            return redirect()->route("admin.notification.management")->with("success", "Notification added successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function editNotifications($id)
    {
        $title = "Edit Notifications";

        $notification = Notifications::find($id);

        $data = compact("title", "notification");

        return view("admin.notification.edit")->with($data);
    }

    public function updateNotifications(Request $request, $id)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "description" => "required",
        ]);

        try {
            $notification = Notifications::findOrFail($id);
            $notification->title = $request->name;
            $notification->description = $request->description;
            $notification->save();

            return redirect()->route("admin.notification.management")->with("success", "Notification updated successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }

    public function deleteNotification($id)
    {
        try {

            $item = Notifications::find($id);
            $item->delete();

            return redirect()->route("admin.notification.management")->with("success", "Notification deleted successfully.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Something went wrong. Please try again later.");
        }
    }


    // Chat management--------------------------
    // public function chatManagement()
    // {
    //     $title = "Chat Management";

    //     $chats = chatCreated::with('userInfo')->get();

    //     $data = compact("title", "chats");

    //     return view("admin.chat.index")->with($data);
    // }

    // public function viewChat($chatId)
    // {

    //     $title = "Chat Details";

    //     // Fetch the chat information based on the chatId
    //     $chat = ChatCreated::with('messages')->find($chatId);

    //     if (!$chat) {
    //         return redirect()->route('admin.chat.management')->with('error', 'Chat not found');
    //     }

    //     $messages = $chat->messages;

    //     $data = compact("title", "chat", "messages");

    //     return view("admin.chat.view")->with($data);
    // }

    // public function transactionManagement()
    // {
    //     $title = "Tansaction Management";

    //     $list = Transactions::with("userInfo", "subscriptionInfo")->latest()->get();

    //     $data = compact("title", "list");

    //     return view("admin.transaction.index")->with($data);
    // }


    // dd show null
    public function viewScentDetail($scentId)
    {
        $scent = Scents::findOrFail($scentId);

        $allReactions = LikeDislike::where('scent_id', $scent->id)->with('user')->get();

        $likedReactions = $allReactions->where('like_dislike', 1);
        $dislikedReactions = $allReactions->where('like_dislike', 0);

        return view('admin.scent-reaction', compact('scent', 'likedReactions', 'dislikedReactions'));
    }
}
