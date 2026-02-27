<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        // Tüm ayarları çekip bir dizi (array) formatına çeviriyoruz ki Blade'de kolay kullanalım
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('settings', compact('settings'));
    }

public function update(Request $request)
    {
        // Resim haricindeki tüm verileri alıyoruz
        $data = $request->except(['_token', 'site_logo']);

        // Eğer kullanıcı yeni bir logo yüklediyse
        if ($request->hasFile('site_logo')) {
            $file = $request->file('site_logo');
            $filename = time() . '_' . $file->getClientOriginalName(); // Benzersiz isim veriyoruz
            
            // Resmi public/uploads/logos klasörüne kaydediyoruz
            $file->move(public_path('uploads/logos'), $filename);
            
            // Veritabanına kaydedilecek yolu belirliyoruz
            $data['site_logo'] = 'uploads/logos/' . $filename;
        }

        // Tüm verileri veritabanında güncelliyoruz
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Ayarlar başarıyla güncellendi!');
    }
}