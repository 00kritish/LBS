<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf; // At the top
 



use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrow;
use App\Models\Signup;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
class BackendController extends Controller
{
    function dashboard(){
        $totalbooks = Book::count();
        $totalcategories = Category::count();
        $borrowrequest = Borrow::count();

        return view('admin.index',compact('totalbooks','totalcategories','borrowrequest'));
    }

    function login(){
        return view('admin.login');
    
    }
    
    function logout()
    {
        session()->forget('username');
        return redirect('admin/login'); // Redirect to the login page
    }
    
    function loggedIn(Request $request)
    {
        $credentials = $request->only('username', 'password');
        $user = User::where('username', $credentials['username'])->first();
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->with('failed', 'Username or Password in incorrect');
        }
    
        // Authentication successful
        // You can set a session variable to indicate that the user is logged in.
        session(['username' => $user->username]);
    
        return redirect('admin/dashboard'); // Redirect to a dashboard or any other route
    }

    function Category(){
        return view('admin.categories');
    }
    function CategoryStore(Request $request){
        $store = new Category;
        $store->name = $request->input('name');

        $store->status = '1';
        $store->save();
          
        return redirect()->back()->with('success', 'Category added successfully');
  
  
      }
  
      function CategoryList(){
          $CategoryList = Category::all();
         
          return view('admin.categorylist',compact('CategoryList'));
      }
  
      function CategoryEdit($id){
          $data = Category::find($id);
          return view('admin.categoryedit',['data'=>$data]);
          
      }
  
      function CategoryUpdate(Request $request){
          $update = Category::find($request->input('id'));
          $update->name = $request->input('name');

          $update->status = '1';
          $update->save();
            
          return redirect('admin/categorylist')->with('update', 'Category updated successfully');
    
    
      }
      function CategoryStatus($id){
           $data = Category::find($id);
  
          if($data){
              if($data->status){
                  $data->status = 0;
              }else{
                  $data->status =1;
              }
  
              $data->save();
          }
          
          return back();
      }
  
      function CategoryDelete($id){
          Category::find($id)->delete();
          return redirect('admin/categorylist')->with('delete', 'Category deleted successfully');
  
  
      }

      function AddAuthor(){

   
        return view('admin.addauthor');
       }
    
       function StoreAuthor(Request $request)
       {
    
        $store = new Author;
    
        $store->author = $request->input('author');
        $store->save();
        return redirect('admin/authorlist')->with('add-author', 'Author added successfully');
    
       }
    
       function AuthorList(){
        $AuthorList = Author::all();
    
        return view('admin/authorlist',compact('AuthorList'));
       }
    
       function AuthorDelete($id){
        Author::find($id)->delete();
        return redirect('admin/authorlist')->with('delete', 'Author deleted successfully');
    
       }

       function AddBook(){
        $CategoryList = Category::where('status','1')->get();
        $AuthorList = Author::all();


        return view('admin.addbook',compact('CategoryList','AuthorList'));
       }
public function BookDelete($id) {
    $book = Book::findOrFail($id);
    $book->delete();

    return redirect()->back()->with('success', 'Book deleted successfully');
}
     
       public function BookStore(Request $request)
       {
           // Validate the request data
           $request->validate([
               'title' => 'required|string|max:255',
               'category_id' => 'required|integer',
               'author_id' => 'required|integer',
               'description' => 'required|string',
               'price' => 'required|numeric',
               'quantity' => 'required|integer',
               'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
           ]);
   
           // Generate slug from title
           $slug = Str::slug($request->title, '-');
   
           // Handle image upload
           if ($request->hasFile('image')) {
               $image = $request->file('image');
               $imageName = time().'.'.$image->getClientOriginalExtension();
               $image->move('upload/images/', $imageName);
           }
   
           // Create a new book
           $book = new Book();
           $book->title = $request->title;
           $book->slug = $slug;
           $book->category_id = $request->category_id;
           $book->author_id = $request->author_id;
           $book->description = $request->description;
           $book->price = $request->price;
           $book->quantity = $request->quantity;
            $book->total_quantity = $request->quantity; 
           $book->image = $imageName ?? null;
           $book->status = '1';
           $book->save();
   
           // Redirect or return response
           return redirect('admin/booklist')->with('success', 'Book added successfully!');
        }
    //    function BookList(){
    //     $books = Book::all();
    //     return view('admin.booklist',compact('books'));
    //    }
function BookList(){
    $books = Book::with('category', 'author')->get(); // eager loading to avoid n+1 issue
    $totalBooks = Book::count();
    $totalQuantity = Book::sum('quantity');

    return view('admin.booklist', compact('books', 'totalBooks', 'totalQuantity'));
}

       public function BookEdit($id) {
        $book = Book::findOrFail($id);
        $CategoryList = Category::all();
        $AuthorList = Author::all();
        return view('admin.bookedit', compact('book', 'CategoryList', 'AuthorList'));
    }


//new book update
public function BookUpdate(Request $request, $id)
{
    // Validate the incoming request
    $request->validate([
        'title' => 'required|string|max:255',
        'category_id' => 'required|integer',
        'author_id' => 'required|integer',
        'description' => 'required|string',
        'price' => 'required|numeric',
        'quantity' => 'required|integer',
        'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
    ]);

    // Find the book record by ID
    $book = Book::findOrFail($id);

    // Generate slug from title
    $slug = \Str::slug($request->title, '-');

    // Handle image upload if a new image is provided
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('upload/images'), $imageName);
        $book->image = $imageName;
    }

    // Update other fields
    $book->title = $request->title;
    $book->slug = $slug;
    $book->category_id = $request->category_id;
    $book->author_id = $request->author_id;
    $book->description = $request->description;
    $book->price = $request->price;

    // Convert quantity to integer
    $quantity = intval($request->quantity);
    $book->quantity = $quantity;

    // Auto-deactivate if quantity is 0
    $book->status = ($quantity === 0) ? 0 : 1;

    // Save the book record
    $book->save();

    // Redirect back with a success message
    return redirect('admin/booklist')->with('success', 'Book updated successfully!');
}





public function BookStatus($id) {
    $book = Book::findOrFail($id);
    $book->status = $book->status == 1 ? 0 : 1;
    $book->save();

    return redirect()->back()->with('success', 'Book status updated successfully');
}

function Borrow(){
    $RequestItem = DB::table('borrows')
        ->join('books', 'borrows.book_id', '=', 'books.id')
        ->join('authors', 'books.author_id', '=', 'authors.id') 
        ->select(
            'books.*', 
            'authors.author as author_name', 
            'borrows.quantity',
            'borrows.user_id as user_id',
            'borrows.status as borrow_status',
            'borrows.id as borrow_id',
            'borrows.approved_date',
            'borrows.returned_date'
        )
        ->get();

    return view('admin.borrow',compact('RequestItem'));
}


public function Approved($id)
{
    $request = Borrow::find($id);
    if ($request) {
        $book = Book::find($request->book_id);
        if ($book && $book->quantity > 0) {
            $request->status = 'Approved';
              $request->approved_date = now(); // <-- Save approved date here
            $request->save();


            $book->quantity -= 1;
            
            // If quantity becomes 0, deactivate book
            if ($book->quantity == 0) {
                $book->status = 0;
            }
            $book->save();

            return redirect()->back()->with('success', 'Request updated to approved and quantity decreased by 1');
        } else {
            return redirect()->back()->with('failed', 'Book not available or quantity is zero');
        }
    } else {
        return redirect()->back()->with('failed', 'Not found');
    }
}


public function Returned($id)
{
    $borrow = Borrow::find($id);

    if (!$borrow) {
        return redirect()->back()->with('failed', 'Borrow record not found.');
    }

    if (!is_null($borrow->returned_date)) {
        $returnedDate = \Carbon\Carbon::parse($borrow->returned_date)->format('Y-m-d H:i');
        return redirect()->back()->with('failed', 'This book was already returned on ' . $returnedDate);
    }

    // Set returned date
    $borrow->returned_date = \Carbon\Carbon::now('Asia/Kathmandu');

    // === Fine Calculation ===
    $fine = 0;
    $baseFine = 100;
    $dailyFine = 10;
    $gracePeriodDays = 7;

    if ($borrow->approved_date) {
        $approvedDate = \Carbon\Carbon::parse($borrow->approved_date)->timezone('Asia/Kathmandu');
        $returnDate = \Carbon\Carbon::parse($borrow->returned_date)->timezone('Asia/Kathmandu');

        $daysBorrowed = $approvedDate->diffInDays($returnDate);

        if ($daysBorrowed > $gracePeriodDays) {
            $extraDays = $daysBorrowed - $gracePeriodDays;
            $fine = $baseFine + ($extraDays * $dailyFine);
        }
    }

    // Cast fine to integer to avoid decimals
    $borrow->fine = (int) $fine;

    // Update book quantity
    $book = \App\Models\Book::find($borrow->book_id);
    if ($book) {
        $book->quantity += 1;
        $book->save();
    }

    $borrow->save();

    return redirect()->back()->with('success', 'Book return confirmed. Fine: Rs. ' . $borrow->fine);
}


//admin page to list users who owes fine
public function FineList()
 {
    $fines = Borrow::where('fine', '>', 0)->get();
    return view('admin.fines', compact('fines'));
}

public function Rejected($id)
{
    $request = Borrow::find($id);
    if ($request) {
        $request->status = 'Returned';

        $request->save();
        
        return redirect()->back()->with('rejected', 'Request updated to rejected');
    } else {
        return redirect()->back()->with('failed', 'Not found');
    }
}

        function Users(){
            $users = Signup::all();

            return view('admin/users',compact('users'));
        }
    
    function UserStatus($id){
        $data = Signup::find($id);

        if($data){
            if($data->status){
                $data->status = 0;
            }else{
                $data->status =1;
            }
 
            $data->save();
        }
        
        return back();
    }

public function BorrowDelete($id)
{
    $borrow = Borrow::find($id);

    if ($borrow) {
        if ($borrow->status == 'Returned'||$borrow->status == 'Cancelled' ) {
            $borrow->delete();
            return redirect()->back()->with('success', 'Borrow record deleted successfully.');
        } else {
            return redirect()->back()->with('warning', 'Only returned borrow records can be deleted.');
        }
    }

    return redirect()->back()->with('rejected', 'Borrow record not found.');
}


public function markAsReturned($id)
{
    $borrow = Borrow::find($id);

    if ($borrow->user_returned_status != 'Returned') {
        return redirect()->back()->with('warning', 'User has not returned the book yet!');
    }

    $borrow->status = 'Returned';
    $borrow->save();

    return redirect()->back()->with('success', 'Book marked as returned by admin.');
}

public function userReturnBook($id) {
    $borrow = Borrow::find($id);
    $borrow->user_returned_status = 'Returned';
    $borrow->save();

    return redirect()->back()->with('success', 'You have returned the book. Wait for admin confirmation.');
}

}





