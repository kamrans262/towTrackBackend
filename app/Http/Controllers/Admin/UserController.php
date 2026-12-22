<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        // $users = User::user()->latest()->get();
        return view('admin.users.index');
    }

    public function getUsers(Request $request)
    {
        if ($request->ajax()) {
            $users = User::user()->latest(); // keep your scope 'user()' logic

            return DataTables::of($users)
                ->addIndexColumn()
                ->addColumn('avatar', function ($row) {
                    return '<img src="' . $row->avatar . '" alt="Avatar" class="rounded-circle" width="40" height="40">';
                })
                ->addColumn('status', function ($row) {
                    $badgeClass = $row->status == 'active' ? 'success' : 'danger';
                    return '<span class="badge bg-' . $badgeClass . '">' . ucfirst($row->status) . '</span>';
                })
                ->addColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('d M Y') : '';
                })
                ->addColumn('action', function ($row) {
                    $showUrl = route('admin.users.show', $row->id);
                    $deleteUrl = route('admin.users.destroy', $row->id);
                    return '
                        <a href="' . $showUrl . '" class="btn btn-sm btn-secondary">
                            <i class="bx bxs-show"></i>
                        </a>
                        <button onclick="deleteEntry(this, \'' . $deleteUrl . '\')" class="btn btn-sm btn-danger">
                            <i class="bx bxs-trash"></i>
                        </button>
                    ';
                })
                ->rawColumns(['avatar', 'status', 'action'])
                ->make(true);
        }
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function show($id)
    {
        $user = User::where('id',$id)->firstOrFail();
        $payouts = $user->payoutRequests ?? [];
        return view('admin.users.show',get_defined_vars());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
        ]);

        User::create($request->all());

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
        ]);

        $user->update($request->all());

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['status' => 'User deleted successfully.']);
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
