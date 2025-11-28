<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact; // ← お問い合わせモデルを使う場合

class AdminController extends Controller
{
    // 一覧表示
    public function index(Request $request)
    {
        $contacts = Contact::with('category')->paginate(7);
        return view('admin.index', compact('contacts'));
    }

    // 検索機能
    public function search(Request $request)
    {
        $query = Contact::with('category');

        // キーワード（名前 + メール）//
        if ($request->filled('keyword')) {
        $keyword = $request->keyword;

          $query->where(function($q) use ($keyword) {
            $q->where('last_name', 'like', "%{$keyword}%")
              ->orWhere('first_name', 'like', "%{$keyword}%")
              ->orWhereRaw("CONCAT(last_name, first_name) LIKE ?", ["%{$keyword}%"])
              ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        // 性別 // 
        if ($request->filled('gender')) {
        $query->where('gender', $request->gender);
        }

        // カテゴリ
        if ($request->filled('type')) {
        $query->whereHas('category', function ($q) use ($request) {
            $q->where('contact', $request->type);
            });
        }

        // 日付
        if ($request->filled('date')) {
        $query->whereDate('created_at', $request->date);
        }

        $contacts = $query->paginate(7)->appends($request->query());
        return view('admin.index', compact('contacts'));
    }

    public function delete($id) {
        contact::findOrFail($id)->delete();
        return redirect()->route('admin.index')->with('message', '削除しました');
    }
    
    public function export()
    {
        $contacts = Contact::with('category')->get();
        
        $csvData = "お名前,性別,メールアドレス,電話番号,住所,建物名,お問い合わせの種類,お問い合わせ内容\n";
        
        foreach ($contacts as $contact) {
            
            $csvData .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s,%s\n",
                $contact->full_name,
                $contact->gender_text,
                $contact->email,
                $contact->tel,
                $contact->address,
                $contact->building ?? '',
                $contact->category->contact ?? '',
                str_replace(["\r", "\n"], ' ', $contact->detail)
            );
        }
        
        $filename = 'contacts_' . date('Ymd_His') . '.csv';
        
        return response($csvData)
        ->header('Content-Type', 'text/csv')
        ->header('Content-Disposition', "attachment; filename=$filename");
    }

}
