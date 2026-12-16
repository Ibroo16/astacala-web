<?php

namespace App\Http\Controllers;

/**
 * Halaman panel (dashboard, kelola kartu/misi, riwayat sesi).
 * Controller ini hanya menampilkan kerangka halaman. Semua data dibaca,
 * ditambah, diubah, dan dihapus oleh public/js/panel.js melalui REST API.
 */
class PanelController extends Controller
{
    public function dashboard()
    {
        return view('panel.dashboard');
    }

    public function profile()
    {
        return view('panel.profile');
    }

    public function activity()
    {
        return view('panel.activity');
    }

    public function cards()
    {
        return view('panel.cards.index');
    }

    public function cardForm(?int $id = null)
    {
        return view('panel.cards.form', compact('id'));
    }

    public function missions()
    {
        return view('panel.missions.index');
    }

    public function missionForm(?int $id = null)
    {
        return view('panel.missions.form', compact('id'));
    }

    public function sessions()
    {
        return view('panel.sessions.index');
    }

    public function sessionShow(int $id)
    {
        return view('panel.sessions.show', compact('id'));
    }
}
