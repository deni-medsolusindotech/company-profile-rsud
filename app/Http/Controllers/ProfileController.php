<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function profile(){
        return view('profil.index');
    }

    public function dokter_jadwal(){
        return view('profil.dokter_jadwal');
    }

    public function informasi_tempat_tidur(){
        return view('info.informasi_tempat_tidur');
    }
    public function kontak(){
        return view('profil.kontak');
    }
    public function tarif_pelayanan(){
        return view('info.tarif_pelayanan');
    }
    public function portal_berita(){
        return view('info.portal_berita');
    }
    public function galleri(){
        return view('info.galleri');
    }
    public function hukum(){
        return view('profil.hukum');
    }
    public function struktur_organisasi(){
        return view('info.struktur_organisasi');
    }


    public function pelayanan_rujukan(){
        return view('pelayanan.rujukan');
    }
    public function pelayanan_ambulance(){
        return view('pelayanan.ambulance');
    }
    public function pelayanan_rawat_jalan(){
        return view('pelayanan.rawat-jalan');
    }
    public function pelayanan_rawat_inap(){
        return view('pelayanan.rawat-inap');
    }
    public function pelayanan_rawat_intensif(){
        return view('pelayanan.rawat-intensif');
    }
    public function pelayanan_gawat_darurat(){
        return view('pelayanan.gawat-darurat');
    }
    public function pelayanan_bedah_sentral(){
        return view('pelayanan.bedah-sentral');
    }
    public function pelayanan_radiologi(){
        return view('pelayanan.radiologi');
    }
    public function pelayanan_laboratorium(){
        return view('pelayanan.laboratorium');
    }
    public function pelayanan_farmasi(){
        return view('pelayanan.farmasi');
    }
    public function pelayanan_administrasi_pembayaran(){
        return view('pelayanan.administrasi-pembayaran');
    }

    public function pengaduan(){
        return view('profil.pengaduan');
    }
}
