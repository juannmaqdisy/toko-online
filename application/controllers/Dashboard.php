<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function index()
    {
        $this->data['judul_halaman'] = 'Dashboard';

        // Load semua model yang diperlukan untuk menghitung data statistik
        $this->load->model('Kategori_model');
        $this->load->model('Produk_model');
        $this->load->model('Stok_model');      // Digunakan untuk ringkasan stok menipis & habis
        $this->load->model('Transaksi_model'); // Digunakan untuk menghitung jumlah penjualan harian

        // Oper data master ke view
        $this->data['total_kategori']  = $this->Kategori_model->hitung_semua();
        $this->data['total_produk']    = $this->Produk_model->hitung_semua();

        // Oper data ringkasan kondisi stok (berisi total_menipis, total_habis, dsb)
        $this->data['ringkasan']       = $this->Stok_model->ringkasan_stok();

      

        $this->data['content_view'] = 'dashboard/index';
        $this->load->view('layouts/main', $this->data);
    }
}