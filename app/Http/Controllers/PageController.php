<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function processLogin(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        $accounts = [
            ['username' => 'habibah', 'password' => '12345'],
            ['username' => 'bibung', 'password' => 'bibung123'],
            ['username' => 'user', 'password' => 'user123'],
        ];

        $isValid = false;

        foreach ($accounts as $acc) {
            if ($acc['username'] === $username && $acc['password'] === $password) {
                $isValid = true;
                break;
            }
        }

        if ($isValid) {
            return redirect()->route('dashboard', ['username' => $username]);
        } else {
            return redirect()->route('login')->with('error', 'Username atau Password salah!');
        }
    }

    public function dashboard(Request $request)
    {
        $username = $request->query('username');

        if (!$username) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        return view('dashboard', compact('username'));
    }

    public function pengelolaan(Request $request)
    {
        $username = $request->query('username');
        if (!$username) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        $merch = [
            ['nama' => 'Keychain Byeon Woo Seok', 'harga' => '25.000', 'deskripsi' => 'Keychain akrilik lucu ukuran 5cm', 'gambar' => asset('assets/keychain_byeon_woo_seok.jpeg')],
            ['nama' => 'Photocard Holder', 'harga' => '15.000', 'deskripsi' => 'Photocard holder tema y2k', 'gambar' => asset('assets/poca_holder.jpeg')],
            ['nama' => 'Totebag Tomorrow x Together', 'harga' => '50.000', 'deskripsi' => 'Totebag canvas premium', 'gambar' => asset('assets/totebag_txt.jpeg')],
            ['nama' => 'Sticker Set Day6', 'harga' => '10.000', 'deskripsi' => '1 set isi 10 sticker vinyl waterproof', 'gambar' => asset('assets/sticker_set_day6.jpeg')],
        ];

        return view('pengelolaan', compact('merch', 'username'));
    }

    public function profile(Request $request)
    {
        $username = $request->query('username');
        if (!$username) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        $profiles = [
            'habibah' => [
                'nama' => 'Habibah Zulfa',
                'fandom' => 'BTS, BLACKPINK, Seventeen',
                'role' => 'Admin',
                'bio' => 'Spreading love, one merch at a time'
            ],
            'bibung' => [
                'nama' => 'Ini Bibunggg',
                'fandom' => 'Multifandom',
                'bio' => 'Buy now, regret never 💸'
            ],
            'user' => [
                'nama' => 'User Pembaik',
                'fandom' => 'NCT, Enhypen, Twice',
                'bio' => 'K-Pop merch enthusiast'
            ],
        ];

        $profile = $profiles[$username] ?? [
            'nama' => 'User Tidak Dikenal',
            'fandom' => '-',
            'role' => 'Guest',
            'bio' => 'Belum ada data profil tersedia.'
        ];

        return view('profile', compact('username', 'profile'));
    }

    public function howtoorder(Request $request)
    {
        $username = $request->query('username');
        if (!$username) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        return view('howtoorder', compact('username'));
    }
}
