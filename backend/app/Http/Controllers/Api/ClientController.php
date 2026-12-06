<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
class ClientController extends Controller {
 public function index(){return response()->json(Client::all());}
 public function store(Request $r){
  $d=$r->validate(['nom'=>'required|string|max:255','ville'=>'required|string|max:255','email'=>'required|email|max:255']);
  return response()->json(Client::create($d),201);}
 public function update(Request $r,Client $client){
  $d=$r->validate(['nom'=>'required|string|max:255','ville'=>'required|string|max:255','email'=>'required|email|max:255']);
  $client->update($d);return response()->json($client);}
 public function destroy(Client $client){$client->delete();return response()->noContent();}
}