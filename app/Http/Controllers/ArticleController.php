<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Http\Requests\ArticleRequest;
use Illuminate\Support\Facades\DB;

class ArticleController extends Controller
{
     public function showList() {
      // インスタンス生成
        $model = new Article();
        $articles = $model->getList();

        return view('list', ['articles' => $articles]);
    
    }

      public function showRegistForm() {
        return view('regist');
    }


    public function registSubmit(ArticleRequest $request) {

     // トランザクション開始
      DB::beginTransaction();

      try {
         // 登録処理呼び出し
         $model = new Article();
         $model->registArticle($request);
         DB::commit();
        } catch (\Exception $e) {
         DB::rollback();
         return back();
       }

      // 処理が完了したらregistにリダイレクト
      return redirect(route('regist'));
    }
  //  <!-- 画像アップロード -->
  public function(Request $request) {
	//①画像ファイルの取得
	$image = $request->file('image');
	
	//②画像ファイルのファイル名を取得
	$file_name = $image->getClientOriginalName();
	
	//③storage/app/public/imagesフォルダ内に、取得したファイル名で保存
	$image->storeAs('public/images', $file_name);
	
	//④データベース登録用に、ファイルパスを作成
	$image_path = 'storage/images/' . $file_name;

	//モデルのインスタンス化
	$model = new Article();

	//トランザクション開始
        DB::beginTrasnsaction();
	try{
		//⑤モデルのregistArticle関数を呼び出し。
		$model->registArticle($image_path);
		DB::commit();
	}catch(Exception $e)){
		DB::rollBack();
	}
}
}
