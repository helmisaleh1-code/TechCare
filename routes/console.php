<?php
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
Artisan::command('techcare:admin',function(){
    $name=$this->ask('Nama admin','Administrator');
    $email=$this->ask('Email admin');
    $password=$this->secret('Password (minimal 10 karakter)');
    $v=Validator::make(compact('name','email','password'),['name'=>'required|string|max:100','email'=>'required|email|max:255|unique:users,email','password'=>'required|string|min:10|max:72']);
    if($v->fails()){foreach($v->errors()->all() as $e)$this->error($e);return 1;}
    $user=new User(compact('name','email','password'));$user->role='admin';$user->save();$this->info('Admin berhasil dibuat.');return 0;
})->purpose('Membuat akun admin TechCare');
