<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;



use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\Category;
use App\Models\Signup;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Hash;


class FrontendController extends Controller
{
    function Index(){
        $CategoryList = Category::where('status','1')->get();
        $books = Book::where('status','1')->get();
        return view('index',compact('books','CategoryList'));
    }

    // function Explore(){
    //     $CategoryList = Category::where('status','1')->get();
    //     $explore = Book::where('status','1')->get();
    //     return view('explore',compact('explore','CategoryList'));
    // }
    public function Explore() {
    $CategoryList = Category::where('status', '1')->get();

    $explore = Book::with('author')
        ->where('status', '1')
        ->where('quantity', '>', 0)
        ->get();

    return view('explore', compact('explore', 'CategoryList'));
}
    function CategoryData($id){
        $category = Category::find($id);

if (!$category) {
abort(404);
}

$CategoryList = Book::where('category_id', $category->id)->get();

return view('categories', compact('category', 'CategoryList'));
     }

public function recommend(Request $request)
{
    $userId = Auth::id();

    // Step 1: Get book IDs the user has borrowed
    $borrowedBooks = Borrow::where('user_id', $userId)
                    ->pluck('book_id')
                    ->toArray();

    // If no history, show latest books
    if (empty($borrowedBooks)) {
        $recommendedBooks = Book::with('author')
            ->where('status', 1)
            ->where('quantity', '>', 0)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $title = "Recommended Latest Books";
    } else {
        // Step 2: Get preferred categories and authors
        $preferences = Book::whereIn('id', $borrowedBooks)
            ->select('category_id', 'author_id')
            ->distinct()
            ->get();

        $categoryIds = $preferences->pluck('category_id')->unique();
        $authorIds = $preferences->pluck('author_id')->unique();

        // Step 3: Recommend similar books
        $recommendedBooks = Book::with('author')
            ->where('status', 1)
            ->where('quantity', '>', 0)
            ->whereNotIn('id', $borrowedBooks)
            ->where(function($query) use ($categoryIds, $authorIds) {
                $query->whereIn('category_id', $categoryIds)
                      ->orWhereIn('author_id', $authorIds);
            })
            ->take(10)
            ->get();

        $title = "Books Recommended For You";
    }

    return view('explore', [
        'explore' => $recommendedBooks,
        'title' => $title,
        'CategoryList' => [] // If you use it in Blade
    ]);
}
public function Search(Request $request)
{
    $searchTerm = strtolower($request->input('search'));

    $books = Book::with('author')
        ->where('status', 1)
        ->where('quantity', '>', 0)
        ->where(function($query) use ($searchTerm) {
            $query->where(DB::raw('LOWER(title)'), 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('author', function($q) use ($searchTerm) {
                      $q->where(DB::raw('LOWER(author)'), 'like', '%' . $searchTerm . '%');
                  });
        })
        ->get();

    $title = "Search Results for '{$searchTerm}'";

    return view('explore', compact('books', 'title'))->with('explore', $books);
}


     function BookDetail($id,$slug)
     {
        $Detail = Book::where('id',$id)
        ->where('slug',$slug)->get();
        return view('book',compact('Detail'));
     }
     function Login(){
        $userId = session('id');
        if ($userId) {
        
            return redirect('/');
        }

        return view('login');
     }
    

     function Signup(){
        return view('signup');
     }

     public function Register(Request $request)
     {
         $store = new Signup;
         $store->name = $request->input('name');
         $store->email = $request->input('email');
         $store->mobile = $request->input('mobile');
         $store->password = Hash::make($request->input('password'));
         $store->status='1';
         $store->save();
 
         return redirect()->back()->with('success', 'Signup successful. Please login.');
     }
    public function LoggedIn(Request $request)
{
    $credentials = $request->only('email', 'password');
    $user = Signup::where('email', $credentials['email'])->first();

    if (!$user || !Hash::check($credentials['password'], $user->password)) {
        return back()->with('failed', 'Email or Password is invalid');
    }

    if ($user->status != 1) 
        {
        return back()->with('failed', 'Your account is not active. Please contact support.');
    }

    session([
        'name' => $user->name,
        'id' => $user->id,
    ]);

    return redirect('/');
}

     function Logout()
     {
         session()->forget('name');
         session()->forget('id');
        

         return redirect('login'); 
     }

     function Request(){
        $userId = session('id');
        if (!$userId) {
        
            return redirect('login');
        }
    else {
        $RequestItem = DB::table('borrows')
        ->join('books', 'borrows.book_id', '=', 'books.id')
        ->join('authors', 'books.author_id', '=', 'authors.id') 
        ->select('books.*', 'authors.author as author_name', 'borrows.quantity','borrows.status as borrow_status','borrows.id as borrow_id')
        
        ->where('borrows.user_id', $userId)
        ->get();       
        return view('request',compact('RequestItem'));
    }

     }

     public function ApplyBorrow(Request $request)
     {
         Borrow::create([
             'book_id' => $request->book_id,
             'user_id' => $request->user_id,
             'price' => $request->price,
             'quantity' => $request->quantity,
             'status' => 'Applied', 
            ]);
 
         return response()->json(['success' => 'Borrow request submitted successfully!']);
     }
    function Cancel($id){
        $request = Borrow::find($id);

            if($request->status){
                $request->status = "Cancelled";
                $request->save();

        }
    
    return redirect()->back()->with('message','Book Request Cancelled Successfully');
}

public function ReturnBook($id)
{
    $borrow = Borrow::find($id);
    if (!$borrow) {
        dd('Borrow not found');
    }

    if ($borrow->status != 'Approved') {
        dd('Borrow status not approved:', $borrow->status);
    }

    $borrow->status = 'Returned';
    $borrow->save();

    $book = Book::find($borrow->book_id);
    if (!$book) {
        dd('Book not found');
    }
    $book->save();

    return redirect()->back()->with('message', 'Book returned successfully.');
}
}
