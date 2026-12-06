<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
class ArticleController extends Controller {
 public function index(){return response()->json(Article::all());}
 public function store(Request $r){
  $d=$r->validate(['designation'=>'required|string|max:255','prix'=>'required|numeric|min:0','stock'=>'required|integer|min:0']);
  return response()->json(Article::create($d),201);}
 public function update(Request $r,Article $article){
  $d=$r->validate(['designation'=>'required|string|max:255','prix'=>'required|numeric|min:0','stock'=>'required|integer|min:0']);
  $article->update($d);return response()->json($article);}
 public function destroy(Article $article){$article->delete();return response()->noContent();}
}