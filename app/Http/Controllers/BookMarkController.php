<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book_mark;
use App\Models\Job;

class BookMarkController extends Controller
{
    public function index()
    {
       $bookmarks = Book_mark::with('job')->where('user_id', auth()->id())->get();
       return view('dashboard.User.bookmark', compact('bookmarks'));
    }

  public function store(Job $job)
{
    $exists = Book_mark::where('user_id', auth()->id())
                       ->where('job_id', $job->job_id)
                       ->exists();

    if ($exists) {
        return redirect()->back()->with('error', 'You already bookmarked this job.');
    }

    Book_mark::create([
        'user_id' => auth()->id(),
        'job_id'  => $job->job_id,
    ]);

    return redirect()->back()->with('success', 'Job bookmarked successfully.');
}

    public function destroy(Book_mark $bookmark)
    {

        if ($bookmark->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'You are not authorized to delete this bookmark.');
        }

        $bookmark->delete();

        return redirect()->back()->with('success', 'Bookmark deleted successfully.');
    }


}
