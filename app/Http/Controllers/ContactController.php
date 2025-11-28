<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Contact;
use App\Http\Requests\ContactRequest;

class ContactController extends Controller
{
    // 入力画面
    public function index()
    {
        $categories = Category::all();
        return view('contact.index', compact('categories'));
    }

    // 確認画面
    public function confirm(ContactRequest $request)
    {
        // 電話番号連結
        $tel = $request->tel1 . $request->tel2 . $request->tel3;

        // 入力値まとめ
        $inputs = $request->all();
        $inputs['tel'] = $tel;

        return view('contact.confirm', [
            'inputs' => $inputs,
            'category' => Category::find($request->category_id),
        ]);
    }

    // 完了画面
    public function store(ContactRequest $request)
    {
        // 電話番号連結
        $tel = $request->tel1 . '-' . $request->tel2 . '-' . $request->tel3;

        Contact::create([
            'first_name'  => $request->first_name,
            'last_name'   => $request->last_name,
            'gender'      => $request->gender,
            'email'       => $request->email,
            'tel'         => $tel,
            'address'     => $request->address,
            'building'    => $request->building,
            'category_id' => $request->category_id,
            'detail'      => $request->detail,
        ]);

        return view('contact.thanks');
    }
}
