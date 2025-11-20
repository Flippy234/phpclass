<?php

namespace App\Controllers;

use App\Models\Member;

class Home extends BaseController
{
    public function index(): string
    {
        helper('form');
        return view('homepage');
    }

    public function login(): string
    {
        $rules = [
            'username' => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            $data = array('load_error' => 'true');
            helper('form');
            return view('homepage', $data);
        } else {
            // Hit the database
            // Do work
            $Member = new Member();

            if ($Member->user_login($this->request->getPost('username'), $this->request->getPost('password'))) {
                // Pass
                header("Location: admin");
                exit();
            } else {
                // Fail
                $data = array(
                    'load_error' => 'true',
                    'error_message' => 'Invalid username or password'
                );
                helper('form');
                return view('homepage', $data);
            }
        }
    }

    public function create(): string
    {
        $rules = [
            'username' => 'required|is_unique[memberLogin.memberName]',
            'password' => 'required',
            'password2' => 'required|matches[password]',
            'email' => 'required|valid_email|is_unique[memberLogin.memberEmail]'
        ];
//git
        if (!$this->validate($rules)) {
            $data = array('load_error' => 'true');
            helper('form');
            return view('homepage', $data);
        } else {
            $Member = new Member();
            if ($Member->create_user(
                $this->request->getPost('username'),
                $this->request->getPost('password'),
                $this->request->getPost('password2'),
                $this->request->getPost('email'),
                2
            )) {
                return view('admin_page');
            } else {
                // Fail
                $data = array(
                    'load_error' => 'true',
                    'error_message' => 'Account cannot be created, please try again.');
                helper('form');
                return view('homepage', $data);
            }
        }
    }

    public function play($data): string
    {
        $data = $data * 12;
        echo "Hello world -> " . $data;
        exit();
    }
}