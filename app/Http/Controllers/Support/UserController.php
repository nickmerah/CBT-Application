<?php

namespace App\Http\Controllers\Support;

use App\Http\Requests\UserRequest;
use App\Http\Controllers\Controller;
use App\Interfaces\UserRepositoryInterface;


class UserController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function index()
    {
        $users = $this->userRepository->getAll();

        return view('support.users', compact('users'));
    }

    public function store(UserRequest $request)
    {

        $this->userRepository->store([
            'username' => $request->username,
            'password' => $request->password,
            'user_status' => $request->user_status,
        ]);

        return redirect()->route('support.users.index')
            ->with('success', 'User created successfully.');
    }

    public function show($id)
    {
        $user = $this->userRepository->find($id);

        if (request()->ajax()) {
            return response()->json($user);
        }

        return view('support.users.show', compact('user'));
    }

    public function update(UserRequest $request, $id)
    {
        $data = [
            'username' => $request->username,
            'user_status' => $request->user_status,
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $this->userRepository->update($id, $data);

        return redirect()->route('support.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        $this->userRepository->delete($id);

        return redirect()->route('support.users.index')
            ->with('success', 'User deleted successfully.');
    }


    ### STUDENT SECTION ###
    public function profile()
    {
        $user = auth('web')->user();
        return view('student.biodata', compact('user'));
    }
}
