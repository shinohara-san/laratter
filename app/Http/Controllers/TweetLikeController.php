<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tweet;

class TweetLikeController extends Controller
{
    public function store(Tweet $tweet)
  {
    $tweet->liked()->attach(auth()->id());
    // 送られてきたtweetのID
    // liked 多対多の中間テーブル
    // attach 中間テーブルにデータが入る
    // loginしてるユーザーのID
    return back();
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(Tweet $tweet)
  {
    $tweet->liked()->detach(auth()->id());
    return back();
  }
}
