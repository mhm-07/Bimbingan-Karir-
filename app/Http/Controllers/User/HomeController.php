<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Kategori::all();

        // ✅ Search query dari input navbar: ?q=...
        $search = trim((string) $request->query('q', ''));

        $eventsQuery = Event::withMin('tikets', 'harga')
            ->orderBy('tanggal_waktu', 'asc');

        // ✅ Filter kategori (kode kamu tetap)
        if ($request->has('kategori') && $request->kategori) {
            $eventsQuery->where('kategori_id', $request->kategori);
        }

        // ✅ Filter search (baru)
        if ($search !== '') {
            $eventsQuery->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            })->orWhereHas('kategori', function ($k) use ($search) {
                $k->where('nama', 'like', "%{$search}%");
            });
        }

        $events = $eventsQuery->get();

        // ✅ Kirim variabel ke view (home tidak wajib pakai $search, tapi aman)
        return view('home', compact('events', 'categories', 'search'));
    }
}
