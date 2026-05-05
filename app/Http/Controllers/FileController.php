<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\File;
class Filecontroller extends controller

{
public function index(){
    $files = File::where('user_id', Auth::id());
return view('dashboard')->with('files', $files);
}

public function showUpload(){
return view('upload');
}

public function showFile($id){

}
public function storeFile(request $request){
$request->validate([
    'titre'=>'required',
    'file'=>'required|mimes:pdf,jpg,png,jpeg,docx,ppt,mp3,mp4|max:40000'
 ]);

 if($request->hasFile('file')){
    $request->file('file')->store('uploads','public');
 }


}
public function deleteFule($id){

}
}
