<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalUsers = User::count();
        $activeBorrowings = Borrowing::where('status', 'borrowed')->count();
        $totalReturned = Borrowing::where('status', 'returned')->count();

        // Get recent activities (last 5 borrowings)
        $recentBorrowings = Borrowing::with(['user', 'book'])
                            ->latest()
                            ->take(5)
                            ->get();

        return view('dashboard', compact(
            'totalBooks', 
            'totalUsers', 
            'activeBorrowings', 
            'totalReturned', 
            'recentBorrowings'
        ));
    }
}
