<?php
// app/Http/Controllers/QueueController.php
namespace App\Http\Controllers;

use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QueueController extends Controller
{
    // ---------- FRONTEND ----------
    public function display()
    {
        return view('display');
    }

    public function status()
{
    $current = Queue::where('status', 'called')->first();
    $waiting = Queue::where('status', 'waiting')->orderBy('queue_number')->get();

    return response()->json([
        'current' => $current ? $current->formatted_number : '-',
        'waiting' => $waiting->map(fn ($q) => $q->formatted_number)->values(),
    ]);
}

    // ---------- AUTH ----------
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('queues.index');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function index()
{
    $current = Queue::where('status', 'called')->first();

    $prev = $current
        ? Queue::where('queue_number', '<', $current->queue_number)
               ->where('status', 'done')
               ->orderByDesc('queue_number')
               ->first()
        : Queue::where('status', 'done')->orderByDesc('queue_number')->first();

    $next = $current
        ? Queue::where('queue_number', '>', $current->queue_number)
               ->where('status', 'waiting')
               ->orderBy('queue_number')
               ->first()
        : Queue::where('status', 'waiting')->orderBy('queue_number')->first();

    $waiting = Queue::where('status', 'waiting')->orderBy('queue_number')->get();
    $total   = Queue::count();

    return view('admin.queues', compact('current', 'prev', 'next', 'waiting', 'total'));
}

    public function store(Request $request)
{
    $request->validate([
        'queue_number' => 'required|integer|min:1|unique:queues,queue_number',
    ]);

    Queue::create([
        'queue_number' => $request->queue_number,
        'status'       => 'waiting',
        'called_by'    => null,
    ]);

    return back()->with('success', "Antrian {$request->queue_number} ditambahkan.");
}

    public function next()
{
    Queue::where('status', 'called')->update(['status' => 'done']);

    $next = Queue::where('status', 'waiting')->orderBy('queue_number')->first();

    if ($next) {
        $next->update([
            'status'    => 'called',
            'called_by' => auth()->id(),
        ]);
    }

    return back();
}

    public function prev()
{
    Queue::where('status', 'called')->update([
        'status'    => 'waiting',
        'called_by' => null,
    ]);

    $last = Queue::where('status', 'done')->orderByDesc('queue_number')->first();

    if ($last) {
        $last->update([
            'status'    => 'called',
            'called_by' => auth()->id(),
        ]);
    }

    return back();
}

    public function reset()
    {
        Queue::truncate();
        return back()->with('success', 'Antrian direset.');
    }
}