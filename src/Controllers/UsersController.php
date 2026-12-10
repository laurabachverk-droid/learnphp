<?php

namespace App\\Controllers;

use App\\Models\\User;

class UsersController
{
    public function index()
    {
        $users = User::all();
        $title = 'Users';
        view('users/index', compact('title', 'users'));
    }

    public function create()
    {
        $title = 'Add User';
        view('users/create', compact('title'));
    }

    public function store()
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || User::where('email', $email)) {
            redirect('/admin/users/create');
            return;
        }

        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->password = password_hash($password, PASSWORD_DEFAULT);
        $user->save();

        redirect('/admin/users');
    }

    public function view()
    {
        $user = User::find((int)($_GET['id'] ?? 0));
        if (!$user) { http_response_code(404); echo 'User not found'; return; }
        view('users/view', compact('user'));
    }

    public function edit()
    {
        $user = User::find((int)($_GET['id'] ?? 0));
        if (!$user) { http_response_code(404); echo 'User not found'; return; }
        view('users/edit', compact('user'));
    }

    public function update()
    {
        $user = User::find((int)($_GET['id'] ?? 0));
        if (!$user) { http_response_code(404); echo 'User not found'; return; }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $existing = User::where('email', $email);
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || ($existing && (int)$existing[0]->id !== (int)$user->id)) {
            redirect('/admin/users/edit?id=' . $user->id);
            return;
        }

        $user->name = $name;
        $user->email = $email;
        if (!empty($_POST['password'])) {
            if (strlen($_POST['password']) < 8) {
                redirect('/admin/users/edit?id=' . $user->id);
                return;
            }
            $user->password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }
        $user->save();
        redirect('/admin/users');
    }

    public function delete()
    {
        $user = User::find((int)($_POST['id'] ?? 0));
        if ($user) {
            $user->delete();
        }
        redirect('/admin/users');
    }
}
