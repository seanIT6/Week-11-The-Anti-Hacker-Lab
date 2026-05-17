<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'submitted' => false,
            'userInput' => '',
        ];

        if ($this->request->is('post')) {
            $data['submitted'] = true;
            $data['userInput'] = $this->request->getPost('name') ?? '';
        }

        return view('lab', $data);
    }
}
