<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function ()  {
    return view('pages.home', ["title" => "Home Page"]);
});

Route::get('/contact', function ()  {
    $listofContacts = [
      ["name" => "John Doe", "id" => 1 , "email" => "john@example.com"],
      ["name" => "Jane Smith", "id" => 2, "email" => "jane@example.com"],
      ["name" => "Alice Johnson", "id" => 3, "email" => "alice@example.com"],
      ["name" => "Bob Brown", "id" => 4, "email" => "bob@example.com"],
    ];
    return view('pages.contact', ["contact" => "Contact Page", "list" => $listofContacts]);
});